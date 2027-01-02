async function get_METAR() {
    const response = await fetch(
        `/wp-json/runwayconcept/v1/metar/LSGG`
    );

    if (!response.ok) {
        throw new Error(`API error: ${response.status}`);
    }

    return await response.json();
}

async function init_LSGG_OVERVIEW() {
    const reloadButton = document.getElementById("overview-reload");
    reloadButton.classList.add("loading");
    try {
        const airport = await get_METAR();
        let wdir = airport.wdir;
        let wspd = airport.wspd;
        let infos = 'Q'+airport.altim+' '+airport.wdir+'° / '+airport.wspd+' kts';

        const rwy22 = await headwind(22,wdir,wspd)
        //const rwy04 = await headwind(4,wspd,wspd)

        const response = rwy22.headwind < -8 ? CONCEPT.rwy04 : CONCEPT.rwy22;

        document.getElementById("overview-metar").textContent = airport.rawOb;
        document.getElementById("overview-infos").textContent = infos;
        document.getElementById("overview-concept").textContent = response;
    } catch (error) {
        console.error(error);
    }finally {
        reloadButton.classList.remove("loading");
    }
}

init_LSGG_OVERVIEW().then();

document.getElementById("overview-reload")
    .addEventListener("click", init_LSGG_OVERVIEW);