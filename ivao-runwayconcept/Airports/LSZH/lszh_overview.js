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
        let infos = 'Q'+airport.altim+' '+airport.wdir+'° / '+airport.wspd+' kts';

        const response = await eval_concept(time_component(time().isWeekend,time().hour))

        document.getElementById("lszh-overview-metar").textContent = airport.rawOb;
        document.getElementById("lszh-overview-infos").textContent = infos;
        document.getElementById("lszh-overview-concept").textContent = response + " Concept";
    } catch (error) {
        console.error(error);
    }
}

init();