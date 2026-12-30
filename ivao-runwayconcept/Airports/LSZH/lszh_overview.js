
async function get_METAR() {
    const response = await fetch(
        `/wp-json/runwayconcept/v1/metar/LSZH`
    );

    if (!response.ok) {
        throw new Error(`API error: ${response.status}`);
    }

    return await response.json();
}

function time(){
    const parts = new Intl.DateTimeFormat("de-CH", {
        timeZone: "Europe/Zurich",
        year: "numeric",
        month: "2-digit",
        day: "2-digit",
        hour: "2-digit",
        minute: "2-digit",
        hour12: false
    }).formatToParts(new Date());

    const hour = Number(parts.find(p => p.type === "hour").value);
    const minute = Number(parts.find(p => p.type === "minute").value);

    const year = Number(parts.find(p => p.type === "year").value);
    const month = Number(parts.find(p => p.type === "month").value);
    const day = Number(parts.find(p => p.type === "day").value);

    const weekday = new Date(Date.UTC(year, month - 1, day)).getUTCDay();

    const isSaturday = weekday === 6;
    const isSunday = weekday === 0;
    const isWeekend = isSaturday || isSunday;

    return {isWeekend,hour,minute}
}

function headwind(runway,direction,speed){
    rwy_headings = {
        28: 273,
    }

    const angle = direction - rwy_headings[runway];
    const crosswind = speed * Math.sin(angle);
    const headwind = speed * Math.cos(angle);

    return {headwind,crosswind}
}

function time_component(isWeekend, hour){
    if (!isWeekend) {
        if (hour < 7){
            return CONCEPT.Morning;
        } else if (hour < 21){
            return CONCEPT.Day;
        }else {
            return CONCEPT.Evening;
        }
    } else {
        if (hour < 9){
            return CONCEPT.Morning;
        } else if (hour < 20){
            return CONCEPT.Day;
        } else {
            return CONCEPT.Evening;
        }
    }
}

async function eval_concept(time_comp){
    try{
        const airport = await get_METAR();
        let direction = airport.wdir;
        let speed = airport.wspd;

        switch (time_comp) {
            case CONCEPT.Morning: {
                if (headwind(34,direction,speed) < -5) {
                    if (headwind(28,direction,speed) < -10) return CONCEPT.AltDay;
                    return CONCEPT.Day
                };
                return CONCEPT.Morning;
            }
            case CONCEPT.Day: {
                if (headwind(28,direction,speed) < -10) return CONCEPT.AltDay;
                if (headwind(14,direction,speed) < -14) return CONCEPT.Evening;
                return CONCEPT.Day
            }
            case CONCEPT.Evening: {
                return CONCEPT.Evening
            }
            default: throw new Error("Error: time_comp not supported")
        }
    } catch (error){
        console.error(error);
    }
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