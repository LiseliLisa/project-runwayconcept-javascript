async function get_METAR() {
    const response = await fetch(
        `/wp-json/runwayconcept/v1/metar/LSZH`
    );

    if (!response.ok) {
        throw new Error(`API error: ${response.status}`);
    }

    return await response.json();
}

async function init() {
    try {
        const airport = await get_METAR();

        console.log(airport);
        let wdir = airport.wdir;
        let wspd = airport.wspd;

        let wind = wdir+'° / '+wspd+' kts';

        document.getElementById("lszh-wind").textContent = wind;
    } catch (error) {
        console.error(error);
    }
}

init();