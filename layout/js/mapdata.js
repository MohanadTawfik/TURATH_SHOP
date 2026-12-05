var simplemaps_countrymap_mapdata = {
  main_settings: {
    //General settings
    width: "700", // "500", //'700' or 'responsive'
    // background_color: "#FFFFFF",
    // border_color: "#ffffff",
    background_transparent: "yes",

    //State defaults
    state_description: "State description",
    state_color: "#b78928",
    state_hover_color: "#ad8f4c",
    // state_color: "#88A4BC",
    // state_hover_color: "#3B729F",
    state_url: "",
    border_size: 1.5,
    all_states_inactive: "no",
    all_states_zoomable: "no",

    //Location defaults
    location_description: "العاصمة",
    location_url: "",
    // location_color: "#10080c",
    location_opacity: 0.8,
    location_hover_opacity: 1,
    location_size: 25,
    location_type: "square",
    location_image_source: "frog.png",
    // location_border_color: "#FFFFFF",
    location_border: 2,
    location_hover_border: 2.5,
    all_locations_inactive: "no",
    all_locations_hidden: "no",

    //Label defaults
    label_color: "white",
    label_hover_color: "black",
    // label_color: "#d5ddec",
    // label_hover_color: "#d5ddec",
    label_size: 22,
    label_font: "Arial",
    hide_labels: "no",
    hide_eastern_labels: "no",

    //Zoom settings
    zoom: "no",
    manual_zoom: "no",
    back_image: "no",
    initial_back: "no",
    initial_zoom: "`1",
    initial_zoom_solo: "yes",
    region_opacity: 1,
    region_hover_opacity: 0.6,
    zoom_out_incrementally: "yes",
    zoom_percentage: 0.99,
    zoom_time: 0.5,

    //Popup settings
    popup_color: "white",
    popup_opacity: 0.9,
    popup_shadow: 1,
    popup_corners: 5,
    popup_font: "12px/1.5 Verdana, Arial, Helvetica, sans-serif",
    popup_nocss: "no",

    //Advanced settings
    div: "map",
    auto_load: "yes",
    url_new_tab: "no",
    images_directory: "default",
    fade_time: 0.1,
    link_text: "View Website",
    popups: "detect",
    state_image_url: "",
    state_image_position: "center",
    location_image_url: "",
  },
  state_specific: {
    SAU1096: {
      url: "items.php?page-id=12",
      description: " ",
      name: "نجران",
      image_position: "",
    },
    SAU1097: {
      url: "items.php?page-id=1",
      name: "الرياض",
      description: "",
    },
    SAU1098: {
      url: "items.php?page-id=9",
      name: "الشرقية",
      description: " ",
    },
    SAU845: {
      url: "items.php?page-id=8",
      name: "المدينة المنورة",
      description: " ",
    },
    SAU846: {
      url: "items.php?page-id=2",
      name: "القصيم",
      description: " ",
    },
    SAU847: {
      url: "items.php?page-id=3",
      name: "حائل",
      description: " ",
    },
    SAU848: {
      url: "items.php?page-id=4",
      name: "تبوك",
      description: " ",
    },
    SAU861: {
      url: "items.php?page-id=5",
      name: "الحدود الشمالية",
      description: " ",
    },
    SAU862: {
      url: "items.php?page-id=6",
      name: "الجوف",
      description: " ",
    },
    SAU885: {
      url: "items.php?page-id=13",
      name: "الباحة",
      description: " ",
    },
    SAU886: {
      url: "items.php?page-id=10",
      name: "عسير",
      description: " ",
    },
    SAU887: {
      url: "items.php?page-id=11",
      name: "جازان",
      description: " ",
    },
    SAU888: {
      url: "items.php?page-id=7",
      name: "مكة المكرمة",
      description: " ",
    },
  },
  locations: {
    0: {
      lat: "24.653837",
      lng: "46.715683",
      name: "الرياض",
      image_url: "nn.png",
    },
    1: {
      lat: "24.653837",
      lng: "46.715683",
      name: "الرياض",
      image_url: "nn.png",
    },
  },
  labels: {
    0: {
      name: " نجران",
      parent_id: "SAU1096",
      x: 558.8,
      y: 728,
    },
    1: {
      name: "الرياض",
      parent_id: "SAU1097",
      x: 532.7,
      y: 479.8,
    },
    2: {
      name: "الشرقية",
      parent_id: "SAU1098",
      x: 761.9,
      y: 577.2,
    },
    3: {
      name: "المدينة المنورة",
      parent_id: "SAU845",
      x: 276.3,
      y: 427.2,
    },
    4: {
      name: "القصيم",
      parent_id: "SAU846",
      x: 411.7,
      y: 334,
    },
    5: {
      name: "حائل",
      parent_id: "SAU847",
      x: 333.2,
      y: 253.1,
    },
    6: {
      name: "تبوك",
      parent_id: "SAU848",
      x: 83.1,
      y: 235.6,
    },
    7: {
      name: "الحدود الشمالية",
      parent_id: "SAU861",
      x: 384.4,
      y: 142.9,
    },
    8: {
      name: "الجوف",
      parent_id: "SAU862",
      x: 216,
      y: 135.7,
    },
    9: {
      name: "الباحة",
      parent_id: "SAU885",
      x: 327.5,
      y: 636.6,
    },
    10: {
      name: "عسير",
      parent_id: "SAU886",
      x: 403.7,
      y: 677.9,
    },
    11: {
      name: "جازان",
      parent_id: "SAU887",
      x: 389.3,
      y: 777.5,
    },
    12: {
      name: "مكة المكرمة",
      parent_id: "SAU888",
      x: 340.8,
      y: 545.8,
    },
  },
  legend: {
    entries: [
      {
        name: "",
        color: "red",
        type: "location",
        shape: "circle",
        ids: "SAU1098",
      },
    ],
  },
  regions: {
    0: {
      states: ["1"],
      description: "xcz",
    },
  },
  data: {
    data: {
      SAU1096: "location",
    },
  },
};
