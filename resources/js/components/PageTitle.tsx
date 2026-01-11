import { Affix, Typography } from "antd"
import React from "react";

type PropsType = {
  affix?: boolean
  actions?: any
  children: any
}

const PageTitle: React.FC<PropsType> = ({ children, actions, affix = false }) => {
  const content = (
    <div className="page-title" style={{ position: "relative" }}>
      <Typography.Title className="page-title" level={3}>{children}</Typography.Title>
      <div className="actions">{actions}</div>
    </div>
  )

  return affix ? <Affix className="page-title-affix" offsetTop={-23}>{content}</Affix> : content
}

export default PageTitle
