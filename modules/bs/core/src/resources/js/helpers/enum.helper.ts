import app from "@bs/core/Config";
import {EnumProto} from "@/types/global.type";

const enumHelper= {
    getOptions: (name) => {
        const enumList: EnumProto<any> = app.enums[name]

        return enumList.values().map(value => ({
            value: value,
            label: enumList.label(value)
        }))
    }
}

export default enumHelper
