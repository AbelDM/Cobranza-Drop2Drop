<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('normalize_role')) {
  function normalize_role($rol)
  {
    $rol = strtolower(trim((string) $rol));
    if ($rol === 'administrador' || $rol === 'super_admin') {
      return 'super_admin';
    }
    if ($rol === 'jefe') {
      return 'jefe';
    }
    return 'cobrador';
  }
}

if (!function_exists('role_label')) {
  function role_label($rol)
  {
    switch (normalize_role($rol)) {
      case 'super_admin':
        return 'Super Admin';
      case 'jefe':
        return 'Jefe';
      case 'cobrador':
      default:
        return 'Cobrador';
    }
  }
}

if (!function_exists('role_badge_class')) {
  function role_badge_class($rol)
  {
    switch (normalize_role($rol)) {
      case 'super_admin':
        return 'badge-danger';
      case 'jefe':
        return 'badge-warning';
      case 'cobrador':
      default:
        return 'badge-info';
    }
  }
}

if (!function_exists('current_role')) {
  function current_role()
  {
    $CI =& get_instance();
    return normalize_role($CI->session->userdata('rol'));
  }
}

if (!function_exists('has_role')) {
  function has_role($roles)
  {
    if (!is_array($roles)) {
      $roles = [$roles];
    }
    return in_array(current_role(), $roles, true);
  }
}
