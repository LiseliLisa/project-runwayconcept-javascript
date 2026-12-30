const airports = ['LSZH', 'LSGG'];

async function get_METAR(airport) {
    const response = await fetch(
        `/wp-json/runwayconcept/v1/metar/${airport}`
    );

    if (!response.ok) {
        throw new Error(`API error: ${response.status}`);
    }

    return await response.json();
}

async function init() {
    try {
        const lszh = await get_METAR(airports[0]);

        console.log(lszh);

        document.getElementById("metar").textContent = lszh.rawOb;
    } catch (error) {
        console.error(error);
    }
}

init();