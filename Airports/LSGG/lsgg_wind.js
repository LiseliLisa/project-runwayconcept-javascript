async function init() {
    try {
        const airport = await get_METAR();

        console.log(airport);
        let wdir = airport.wdir;
        let wspd = airport.wspd;

        let wind = wdir+'° / '+wspd+' kts';

        document.getElementById("lsgg-wind").textContent = wind;
    } catch (error) {
        console.error(error);
    }
}

init();