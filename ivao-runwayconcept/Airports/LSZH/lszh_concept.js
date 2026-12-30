async function init() {
    try {

        const response = await eval_concept(time_component(time().isWeekend,time().hour))

        document.getElementById("lszh-concept").textContent = response + " Concept";
    } catch (error) {
        console.error(error);
    }
}

init();