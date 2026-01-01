<!DOCTYPE html>
<html>
<head>
  	<meta charset="utf-8">
  	<meta http-equiv="X-UA-Compatible" content="IE=edge">
  	<title>Admin Panel</title>
  	<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  	
  	<!-- Modern Fonts -->
  	<link rel="preconnect" href="https://fonts.googleapis.com">
  	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  	
  	<!-- Icons -->
  	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  	
  	<!-- Bootstrap -->
  	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  	
  	<!-- DataTables -->
  	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.0/css/dataTables.bootstrap5.min.css">
  	
  	<!-- Chart.js -->
  	<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
  	
  	<style>
  	:root {
  	  --primary: #6366f1;
  	  --primary-dark: #4f46e5;
  	  --secondary: #f1f5f9;
  	  --accent: #10b981;
  	  --text: #1e293b;
  	  --text-light: #64748b;
  	  --border: #e2e8f0;
  	  --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
  	}
  	
  	body {
  	  font-family: 'Inter', sans-serif;
  	  background: #fafafa;
  	  color: var(--text);
  	}
  	
  	.admin-sidebar {
  	  position: fixed;
  	  left: 0;
  	  top: 0;
  	  width: 250px;
  	  height: 100vh;
  	  background: white;
  	  box-shadow: var(--shadow);
  	  overflow-y: auto;
  	  z-index: 1000;
  	}
  	
  	.admin-header {
  	  background: var(--primary);
  	  color: white;
  	  padding: 1.5rem;
  	  text-align: center;
  	  font-size: 1.25rem;
  	  font-weight: 700;
  	}
  	
  	.admin-menu {
  	  list-style: none;
  	  padding: 1rem 0;
  	  margin: 0;
  	}
  	
  	.admin-menu li a {
  	  display: block;
  	  padding: 0.75rem 1.5rem;
  	  color: var(--text);
  	  text-decoration: none;
  	  transition: all 0.2s;
  	}
  	
  	.admin-menu li a:hover, .admin-menu li a.active {
  	  background: var(--secondary);
  	  color: var(--primary);
  	  border-left: 3px solid var(--primary);
  	}
  	
  	.admin-content {
  	  margin-left: 250px;
  	  padding: 2rem;
  	}
  	
  	.stat-card {
  	  background: white;
  	  border-radius: 1rem;
  	  padding: 1.5rem;
  	  box-shadow: var(--shadow);
  	  margin-bottom: 1.5rem;
  	}
  	
  	.stat-value {
  	  font-size: 2rem;
  	  font-weight: 700;
  	  color: var(--primary);
  	}
  	
  	.stat-label {
  	  color: var(--text-light);
  	  font-size: 0.9rem;
  	}
  	
  	.card {
  	  border: none;
  	  border-radius: 1rem;
  	  box-shadow: var(--shadow);
  	}
  	
  	.btn-primary {
  	  background: var(--primary);
  	  border: none;
  	}
  	
  	.btn-primary:hover {
  	  background: var(--primary-dark);
  	}
  	</style>
</head>
