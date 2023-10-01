# Run this page in terminal using python -m streamlit run homepage.py

import streamlit as st
import os
import numpy as np

# Set page configuration
st.set_page_config(page_title="INF2003", layout="wide", page_icon="💯")

# Center-align the button in the sidebar
if "show_additional_pages" not in st.session_state:
    st.session_state.show_additional_pages = False

st.header("The Daily Grind Oasis")


