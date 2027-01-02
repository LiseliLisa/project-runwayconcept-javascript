const CONCEPT = {
    rwy22: "Runway 22",
    rwy04: "Runway 04",
}

async function get_METAR() {
    const response = await fetch(
        `/wp-json/runwayconcept/v1/metar/LSGG`
    );

    if (!response.ok) {
        throw new Error(`API error: ${response.status}`);
    }

    return await response.json();
}
function headwind(runway,direction,speed){
    rwy_headings = {
        22: 223,
        4: 43,
    }

    const angle = (direction - rwy_headings[runway]) * Math.PI / 180;
    const crosswind = speed * Math.sin(angle);
    const headwind = speed * Math.cos(angle);

    return {headwind,crosswind}
}