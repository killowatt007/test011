import React from "react";
import NumberFormat from "@bs/core/components/ui/NumberFormat";

type PropsType = {
    balance: number
}

const ClientBalance: React.FC<PropsType> = ({ balance }) => {
    return (
        <div style={{color: balance < 0 ? '#dc3545' : '#3da745', fontWeight: 500}}>
            <NumberFormat value={balance} money/>
        </div>
    )
}

export default ClientBalance
