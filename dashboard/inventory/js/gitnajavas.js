// SIDEBAR TOGGLE

var sidebarOpen = false;
var sidebar = document.getElementById("sidebar");

function openSidebar() {
  if (!sidebarOpen) {
    sidebar.classList.add("sidebar-responsive");
    sidebarOpen = true;
  }
}

function closeSidebar() {
  if (sidebarOpen) {
    sidebar.classList.remove("sidebar-responsive");
    sidebarOpen = false;
  }
}

// ---------- CHARTS ---------- //

// Bar Chart

var barChartOptions = {
  series: [
    {
      data: [1, 2, 3, 4],
    },
  ],
  chart: {
    type: "bar",
    height: 350,
    toolbar: {
      show: false,
    },
  },
  colors: ["#246dec", "#cc3c43", "#367952", "#4f35a1"],
  plotOptions: {
    bar: {
      distributed: true,
      borderRadius: 4,
      horizontal: false,
      columnWidth: "40%",
    },
  },
  dataLabels: {
    enabled: false,
  },
  xaxis: {
    categories: ["Return", "Distribute", "Waste", "Sales"],
  },
  yaxis: {
    title: {
      text: "hatdog",
    },
  },
};

var barChart = new ApexCharts(
  document.querySelector("#bar-chart"),
  barChartOptions
);
barChart.render();

// Area Chart

var areaChartOptions = {
  series: [
    {
      name: "Purchase Orders",
      data: [23, 27, 22, 26, 45, 54, 24],
    },
    {
      name: "Sales Orders",
      data: [43, 11, 12, 14, 10, 10, 30],
    },
  ],
  chart: {
    height: 350,
    type: "area",
    toolbar: {
      show: false,
    },
  },
  colors: ["#4f35a1", "#246dec"],
  dataLabels: {
    enabled: false,
  },
  stroke: {
    curve: "smooth",
  },
  labels: ["Aug", "Sept", "Oct", "Nov", "Dec", "Jan", "Feb"],
  markers: {
    size: 0,
  },
  yaxis: [
    {
      title: {
        text: "Purchase Order",
      },
    },
    {
      opposite: true,
      title: {
        text: "Sales Order",
      },
    },
  ],
  tooltip: {
    shared: true,
    intersect: false,
  },
};

var areaChart = new ApexCharts(
  document.querySelector("#area-chart"),
  areaChartOptions
);
areaChart.render();
