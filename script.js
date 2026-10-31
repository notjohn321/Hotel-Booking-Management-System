
function PressedButton()
{
    document.getElementById("first_div").classList.add("hidden");
    document.getElementById("first_div").classList.remove("visible");

    document.getElementById("second_div").classList.add("visible");
    document.getElementById("second_div").classList.remove("hidden");
}

function PressedButton2()
{
    document.getElementById("first_div").classList.add("visible");
    document.getElementById("first_div").classList.remove("hidden");

    document.getElementById("second_div").classList.add("hidden");
    document.getElementById("second_div").classList.remove("visible");
}