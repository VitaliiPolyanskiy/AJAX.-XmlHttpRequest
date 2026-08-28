document.addEventListener("DOMContentLoaded", () => {
    const sendBtn = document.getElementById("sendBtn");
    const firstInput = document.getElementById("firstNumber");
    const secondInput = document.getElementById("secondNumber");
    const resultBox = document.getElementById("myDivElement");

    const showMessage = (text, type = "success") => {
        resultBox.className = `result-box ${type}`;
        resultBox.textContent = text;
    };

    const loadHandler = () => {
        const num1 = firstInput.value.trim();
        const num2 = secondInput.value.trim();

        if (num1 === "" || num2 === "") {
            showMessage("Будь ласка, заповніть обидва поля.", "error");
            return;
        }

        const xmlHttp = new XMLHttpRequest();
        // Формування параметрів для POST-запиту
        const params = `firstNumber=${encodeURIComponent(num1)}&secondNumber=${encodeURIComponent(num2)}`;

        xmlHttp.open("POST", "POST-request.php", true);
        
        // Обов'язковий заголовок для POST-запиту з параметрами у тілі
        xmlHttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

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
                        showMessage(`Сервер відповів: ${message}`, "success");
                    }
                } catch (e) {
                    showMessage(`Помилка обробки відповіді: ${e.message}`, "error");
                }
            } else {
                showMessage(`Проблеми з отриманням даних: ${xmlHttp.statusText}`, "error");
            }
        };

        xmlHttp.onerror = () => {
            showMessage("Немає підключення до сервера.", "error");
        };

        // Відправка параметрів у тілі запиту
        xmlHttp.send(params);
    };

    sendBtn.addEventListener("click", loadHandler);
});