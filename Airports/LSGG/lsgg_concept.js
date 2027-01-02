async function init() {
    try {
        const airport = await get_METAR();

        console.log(airport);
        let wdir = airport.wdir;
        let wspd = airport.wspd;

        const rwy22 = await headwind(22,wdir,wspd)
        //const rwy04 = await headwind(4,wspd,wspd)


        document.getElementById("lsgg-concept").textContent = rwy22.headwind < -8 ? CONCEPT.rwy04 : CONCEPT.rwy22;
    } catch (error) {
        console.error(error);
    }
}

init().then();