import Select, {SelectFieldProps} from "@bs/core/components/ui/form/field/Select";
import {SearchOutlined} from "@ant-design/icons";
import {systemService} from "@/services/system.service";

export interface Props extends SelectFieldProps {
    service: string
}

const SearchOptionsSelect: React.FC<Props> = ({service, ...props}) => {
    return (
        <Select
            {...props}
            suffixIcon={<SearchOutlined/>}
            notFoundContent={false}
            searchDelay
            highlight
            ajaxData={async value => (await systemService.searchOptions(service, value)).options}
        />
    )
}

export default SearchOptionsSelect
