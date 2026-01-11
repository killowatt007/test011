import lodash from 'lodash'

const arrayHelper= {
    isEqual: (var1, var2) => {
        return lodash.isEqual(var1, var2)
    },

    get: (obj, path, defaultValue) => {
        return lodash.get(obj, path, defaultValue)
    },

    set: (obj, path, value) => {
        lodash.setWith(obj, path, value, (nsValue) => {
            if (!lodash.isObject(nsValue)) return {}
        })

        return obj
    },

    remove: (obj, path) => {
        lodash.unset(obj, path)
        return obj
    }
}

export default arrayHelper
