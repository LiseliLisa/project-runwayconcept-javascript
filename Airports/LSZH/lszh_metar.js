async function init() {
    try {
        const airport = await get_METAR();

        console.log(airport);

        document.getElementById("lszh-metar").textContent = airport.rawOb;
    } catch (error) {
        console.error(error);
    }
}

init();