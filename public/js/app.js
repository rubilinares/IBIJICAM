"use strict";

const cameras = document.querySelectorAll(".video");
const cameraDropdowns = document.querySelectorAll(".camera-dropdown");
const canvases = document.querySelectorAll(".canvas");
const photo = document.querySelectorAll(".foto");
const captureButtons = document.querySelectorAll(".capture-button");

let mediaStreams = [];

const constraints = {
  video: true,
  audio: false,
};

const getVideo = async () => {
  try {
    const devices = await navigator.mediaDevices.enumerateDevices();
    const videoDevices = devices.filter((device) => device.kind === "videoinput");

    for (let i = 0; i < cameras.length; i++) {
      const stream = await navigator.mediaDevices.getUserMedia(constraints);
      mediaStreams.push(stream);
      handleSuccess(stream, i);
      initCameraDropdown(videoDevices, i);
    }
  } catch (error) {
    console.log(error);
  }
};

const handleSuccess = (stream, index) => {
  cameras[index].srcObject = stream;
  cameras[index].play();
};

const switchCamera = async (deviceId, index) => {
  try {
    mediaStreams[index].getTracks().forEach((track) => track.stop());
    constraints.video = { deviceId: { exact: deviceId } };
    const stream = await navigator.mediaDevices.getUserMedia(constraints);
    mediaStreams[index] = stream;
    handleSuccess(stream, index);
  } catch (error) {
    console.log(error);
  }
};

const initCameraDropdown = (videoDevices, index) => {
  const dropdown = cameraDropdowns[index];

  // Limpiamos el menú desplegable antes de agregar las opciones
  dropdown.innerHTML = "";

  // Agregar opción por defecto (todas las cámaras)
  const defaultOption = document.createElement("option");
  defaultOption.value = "";
  defaultOption.text = "Seleccionar cámara";
  dropdown.appendChild(defaultOption);

  videoDevices.forEach((device) => {
    const option = document.createElement("option");
    option.value = device.deviceId;
    option.text = device.label || `Cámara ${videoDevices.indexOf(device) + 1}`;
    dropdown.appendChild(option);
  });

  dropdown.addEventListener("change", (event) => {
    const selectedDeviceId = event.target.value;
    switchCamera(selectedDeviceId, index);
  });
};

captureButtons.forEach((button, index) => {
  button.addEventListener("click", () => {
    let context = canvases[index].getContext("2d");
    context.drawImage(cameras[index], 0, 0, 420, 340);
    let data = canvases[index].toDataURL("image/png");
    photo[index].setAttribute("src", data);
  });
});

getVideo();