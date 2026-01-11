import arrayHelper from "@bs/core/helpers/array.helper";
import app from "@bs/core/Config";

const Lang = {
    get(key: string) {
        return arrayHelper.get(app.lang, key)
    }
}

export default Lang





