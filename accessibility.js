
const root = document.documentElement;

//key : ID name
//array : css variable name & unit
const settings = {
    "font-size": ["--font-size", "px"],
    "text-weight": ["--text-weight", ""],
    "spacing": ["--spacing", "px"],
    "font-family": ["--font-family", ""],
    "text-color": ["--text-color", ""],
    "background-color": ["--background-color", ""],
    "nav-bar-color": ["--navbar-color", ""],
    "nav-bar-hover-color": ["--hover-color", ""],
    "nav-bar-active-color": ["--active-color", ""],
    "dropdown-color": ["--dropdown-color", ""],
    "dropdown-hover-color": ["--dropdown-hover-color", ""],
    "table-color": ["--table-color", ""],
    "table-background-primary-color": ["--table-primary", ""],
    "table-background-secondary-color": ["--table-secondary", ""]
};

//identifies wehre accessibility settings are stored in localStorage
const storageKey = "accessibilitySettings";


function getSavedSettings() 
{
    try 
    {
        return JSON.parse(localStorage.getItem(storageKey)) || {};
    } 
    catch
    {
        return {};
    }
}

function applySetting(id, value) 
{
    const [variable, unit] = settings[id];

    //update the css variable with the new value
    root.style.setProperty(variable, value + unit);

    //update the input if it exists
    const input = document.getElementById(id);

    if (input) 
    {
        input.value = value;
    }

    //update the output if it exists
    const output = document.getElementById(id + "-output");

    if (output)
    {
        output.textContent = value;
    }
}

//load saved settings on each page
const savedSettings = getSavedSettings();

//applies all the saved id settings
for (const id in savedSettings) 
{
    if (settings[id]) 
    {
        applySetting(id, savedSettings[id]);
    }
}

//listener for changes
for (const id in settings) 
{
    const input = document.getElementById(id);

    if (!input) continue;

    input.addEventListener("input", function () 
    {
        const value = this.value;

        applySetting(id, value);

        //update saved settings
        savedSettings[id] = value;

        localStorage.setItem(
            storageKey,
            JSON.stringify(savedSettings)
        );

    });
}

//allows reset of settings
const resetButton = document.getElementById("reset-settings");

if (resetButton) 
{
    resetButton.addEventListener("click", function () 
    {
        //remove saved settings and reloads page
        localStorage.removeItem(storageKey);
        location.reload();
    });
}
