async function init_LSZH_OVERVIEW() {
    const reloadButton = document.getElementById("lszh-overview-reload");
    reloadButton.classList.add("loading");
    try {
        const airport = await get_METAR();

        let infos = 'Q' + airport.altim + ' ' +
            airport.wdir + '° / ' + airport.wspd + ' kts';

        const currentTime = time();

        const response = await eval_concept(
            time_component(
                currentTime.isWeekend,
                currentTime.hour
            )
        );

        document.getElementById("lszh-overview-metar").textContent = airport.rawOb;

        document.getElementById("lszh-overview-infos").textContent = infos;

        document.getElementById("lszh-overview-concept").textContent = response + " Concept";

    } catch (error) {
        console.error(error);
    }finally {
        reloadButton.classList.remove("loading");
    }
}

init_LSZH_OVERVIEW();

document.getElementById("lszh-overview-reload")
    .addEventListener("click", init_LSZH_OVERVIEW);