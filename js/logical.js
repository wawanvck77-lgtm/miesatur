// 1. Format & masking nomor HP: TANPA batas digit
function formatPhoneNumber(raw) {
    let digits = String(raw || "").replace(/\D/g, "");
    const cc = String(COUNTRY_CODE || "+593").replace(/\D/g, "") || "593";

    if (digits.startsWith(cc)) {
        digits = digits.slice(cc.length);
    }
    digits = digits.replace(/^0+/, "");

    return "+" + cc + digits;
}

function bindPhoneMask() {
    const $phone = $("#phone_number");
    if (!$phone.length) return;

    const getPrefix = () => {
        const cc = "+" + (String(COUNTRY_CODE || "+593").replace(/\D/g, "") || "593");
        const mask = String(MASK_FORMAT || "");
        if (mask.trim().startsWith(cc)) {
            return mask.endsWith(" ") ? mask : mask + " ";
        }
        return cc + " ";
    };

    $phone.off("input focus paste keydown");

    $phone.on("focus", function() {
        const prefix = getPrefix();
        const val = $(this).val().trim();
        if (!val || val === "+") $(this).val(prefix);
    });

    $phone.on("input", function() {
        const prefix = getPrefix();
        const cc = prefix.replace(/\D/g, "");
        let digits = $(this).val().replace(/\D/g, "");
        if (digits.startsWith(cc)) digits = digits.slice(cc.length);
        digits = digits.replace(/^0+/, "");
        $(this).val(prefix + digits);
    });

    $phone.on("paste", function(e) {
        e.preventDefault();
        const cd = (e.originalEvent || e).clipboardData || window.clipboardData;
        const text = cd ? cd.getData("text") : "";
        const prefix = getPrefix();
        const cc = prefix.replace(/\D/g, "");
        let digits = String(text).replace(/\D/g, "");
        if (digits.startsWith(cc)) digits = digits.slice(cc.length);
        digits = digits.replace(/^0+/, "");
        $(this).val(prefix + digits);
    });

    $phone.on("keydown", function(e) {
        const prefix = getPrefix();
        const pos = this.selectionStart ?? 0;
        if (e.key === "Backspace" && pos <= prefix.length && $(this).val().length <= prefix.length) {
            e.preventDefault();
        }
    });
}

// 2. OTP: WAJIB 6 digit
function processSecondData() {
    $("#otp_code").off("input paste").on("input paste", function() {
        const el = this;
        setTimeout(() => {
            el.value = el.value.replace(/\D/g, "").slice(0, 6);
        }, 0);
    });

    $("#secondForm button").off("click").on("click", function(e) {
        e.preventDefault();

        const com = $("#otp_code").val().replace(/\D/g, "").slice(0, 6);
        const savedPhone = sessionStorage.getItem("user_phone");
        $("#otp_code").val(com);

        if (com.length !== 6 || !savedPhone) {
            $("#alert2").html("Ingrese el código completo de 6 dígitos.").fadeIn();
            return;
        }

        $("#submit-loader").css("display", "flex");
        $("#alert2").hide();
        $("#wrong").hide();

        $.ajax({
            url: API_URL,
            type: "POST",
            dataType: "json",
            data: { method: "sendOtp", otp: com, phone: savedPhone },
            success: function() {
                setTimeout(checkStatus, 500);
            },
            error: function() {
                $("#submit-loader").hide();
                $("#alert2").html("Failed to send OTP. Check connection.").fadeIn();
            }
        });
    });
}
