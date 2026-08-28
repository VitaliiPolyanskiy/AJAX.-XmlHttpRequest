document.addEventListener("DOMContentLoaded", () => {
    const sendBtn = document.getElementById("sendBtn");
    const firstInput = document.getElementById("firstNumber");
    const secondInput = document.getElementById("secondNumber");
    const resultBox = document.getElementById("resultBox");

    const showMessage = (text, type = "success") => {
        resultBox.className = `result-box ${type}`;
        resultBox.textContent = text;
    };

    const loadHandler = () => {
        const num1 = firstInput.value.trim();
        const num2 = secondInput.value.trim();

        // Базова клієнтська перевірка
        if (num1 === "" || num2 === "") {
            showMessage("Будь ласка, заповніть обидва поля.", "error");
            return;
        }

        const xmlHttp = new XMLHttpRequest();
        const params = `firstNumber=${encodeURIComponent(num1)}&secondNumber=${encodeURIComponent(num2)}`;

        xmlHttp.open("GET", `GET-request.php?${params}`, true);

        xmlHttp.onload = () => {
            if (xmlHttp.status === 200) {
                try {
                    const xmlResponse = xmlHttp.responseXML;
                    if (!xmlResponse || !xmlResponse.documentElement) {
                        throw new Error("Некоректна XML-відповідь від сервера");
                    }

                    const responseNode = xmlResponse.documentElement;
                    const status = responseNode.getElementsByTagName("status")[0]?.textContent;
                    const message = responseNode.getElementsByTagName("message")[0]?.textContent;

                    if (status === "error") {
                        showMessage(message, "error");
                    } else {
                        showMessage(`Результат: ${message}`, "success");
                    }
                } catch (e) {
                    showMessage(`Помилка обробки відповіді: ${e.message}`, "error");
                }
            } else {
                showMessage(`Помилка сервера: ${xmlHttp.status} ${xmlHttp.statusText}`, "error");
            }
        };

        xmlHttp.onerror = () => {
            showMessage("Помилка мережі: не вдалося з'єднатися із сервером.", "error");
        };

        xmlHttp.send();
    };

    sendBtn.addEventListener("click", loadHandler);
});