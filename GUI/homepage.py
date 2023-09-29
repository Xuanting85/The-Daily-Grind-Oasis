import streamlit as st

# Run this page in terminal using python -m streamlit run homepage.py

import streamlit as st
import os
import numpy as np

# Set page configuration
st.set_page_config(page_title="INF2003", layout="wide", page_icon="💯")

# Center-align the button in the sidebar
if "show_additional_pages" not in st.session_state:
    st.session_state.show_additional_pages = False

st.title("INF2003 Database Systems Project")
st.header("The Daily Grind Oasis")

st.markdown(
    """
    Done by:\n
    👧 ASHLINDER KAUR DO S. AJAIB SINGH [2202636]\n
    👧 LEO EN QI VALERIE                [2202795]\n
    👧 SERI HANZALAH BTE HANIFFAH       [2201601]\n
    👦 SHU HAIJIE                       [2202050]\n
    👧 TEO XUANTING                     [2202217]\n
    👦 TIAN YUE XIAO, BRYON             [2201615]
    """
)

