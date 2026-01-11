import { combineReducers, configureStore } from "@reduxjs/toolkit";
import tabsReducer from "@bs/core/store/reducers/tabsSlice";

const rootReducer = combineReducers({
    tabs: tabsReducer
});

export const store = configureStore({
    reducer: rootReducer
});

export type RootState = ReturnType<typeof rootReducer>;
export type AppDispatch = typeof store.dispatch;
