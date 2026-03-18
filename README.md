# 🎟️ Ticket Booking Counter – FCFS Scheduling Simulator

## 📌 Overview
This project is a **web-based simulation tool** designed to demonstrate how the **First-Come, First-Served (FCFS)** scheduling algorithm works.

It uses a **Ticket Booking Counter** metaphor to simplify and visualize complex CPU scheduling concepts, making them easy to understand for students and beginners.

## 🚀 Core Features

### 🧾 Data Entry
- Users can input:
  - Customer ID
  - Arrival Time
  - Burst Time (service duration)
- Supports custom datasets for flexible simulation


### 📊 Visual Timeline (Gantt Chart)
- Generates a **Gantt Chart**
- Clearly shows:
  - Execution order
  - Start and end times
- Helps visualize how FCFS processes requests sequentially


### ⚙️ Automated Calculations
The system automatically computes:

- **Completion Time (CT)**  
  → Time at which service finishes  

- **Turnaround Time (TAT)**  
  → Total time in system = Completion Time - Arrival Time  

- **Waiting Time (WT)**  
  → Time spent waiting before execution  

### 📈 Performance Analytics
- Displays overall metrics:
  - Average Turnaround Time  
  - Average Waiting Time  
- Helps analyze efficiency of FCFS scheduling



## 🧠 Algorithm Used

### First-Come, First-Served (FCFS)
- Non-preemptive scheduling algorithm  
- Processes tasks in the order they arrive  
- Simple and fair, but may cause longer waiting times  


## 🎯 Purpose

This tool is designed as an **educational resource** to:
- Visualize how FCFS scheduling works  
- Understand queue-based processing  
- Analyze performance metrics in real-time  
- Bridge the gap between theory and practical implementation  


## ▶️ How to Use

1. Clone the repository:
   ```bash
   git clone https://github.com/YOUR-USERNAME/Ticket-Booking-Counter-FCFS.git
