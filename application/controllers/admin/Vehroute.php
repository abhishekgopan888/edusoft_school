<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Vehroute extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('driver_model');
        $this->load->model('attender_model');
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('assign_vehicle', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Transport');
        $this->session->set_userdata('sub_menu', 'vehroute/index');
        $data['title']      = 'Add Vehicle Route';
        $data['title_list'] = 'Recent Vehicle Routes';

        $this->form_validation->set_rules('route_id', $this->lang->line('route'), array('required', array('route_exists', array($this->vehroute_model, 'route_exists')),
        )
        );
        $this->form_validation->set_rules('vehicle[]', $this->lang->line('vehicle'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('driver_id', 'Driver Name', 'trim|required|xss_clean');
        $this->form_validation->set_rules('attender_id', 'Attender Name', 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

        } else {

            $vehicle             = $this->input->post('vehicle');
            $route_id            = $this->input->post('route_id');
            $driver_id           = $this->input->post('driver_id');
            $attender_id         = $this->_resolve_attender_id($this->input->post('attender_id'));
            $vehicle_batch_array = array();
            foreach ($vehicle as $vec_key => $vec_value) {

                $vehicle_array = array(
                    'route_id'    => $route_id,
                    'vehicle_id'  => $vec_value,
                    'driver_id'   => ($driver_id != '') ? $driver_id : null,
                    'attender_id' => ($attender_id != '') ? $attender_id : null,
                );

                $vehicle_batch_array[] = $vehicle_array;
            }

            $this->vehroute_model->add($vehicle_batch_array);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
            redirect('admin/vehroute/index');
        }
        $vehicle_result         = $this->vehicle_model->get();
        $data['vehiclelist']    = $vehicle_result;
        $routeList              = $this->route_model->get();
        $data['routelist']      = $routeList;
        $vehroute_result        = $this->vehroute_model->getRouteVehiclesList();
        $data['vehroutelist']   = $vehroute_result;
        $data['driverlist']     = $this->driver_model->get();
        $data['attenderlist']   = $this->attender_model->get();

        $this->load->view('layout/header', $data);
        $this->load->view('admin/vehroute/vehrouteList', $data);
        $this->load->view('layout/footer', $data);
    }

    public function delete($id)
    {
        $this->vehroute_model->removeByroute($id);
        redirect('admin/vehroute');
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Fees Master';
        $data['id']    = $id;
        $vehroute      = $this->vehroute_model->getRouteVehiclesList($id);
     
        $data['vehroute']   = $vehroute;
        $data['title_list'] = 'Fees Master List';

        $this->form_validation->set_rules(
            'route_id', $this->lang->line('route'), array(
                'required',
                array('route_exists', array($this->vehroute_model, 'route_exists')),
            )
        );
        $this->form_validation->set_rules('vehicle[]', $this->lang->line('vehicle'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('driver_id', 'Driver Name', 'trim|required|xss_clean');
        $this->form_validation->set_rules('attender_id', 'Attender Name', 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $vehicle_result         = $this->vehicle_model->get();
            $data['vehiclelist']    = $vehicle_result;
            $routeList              = $this->route_model->get();
            $data['routelist']      = $routeList;
            $vehroute_result        = $this->vehroute_model->getRouteVehiclesList();
            $data['vehroutelist']   = $vehroute_result;
            $data['driverlist']     = $this->driver_model->get();
            $data['attenderlist']   = $this->attender_model->get();
            $this->load->view('layout/header', $data);
            $this->load->view('admin/vehroute/vehrouteEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {

            $vehicle        = $this->input->post('vehicle');
            $prev_vec_route = $this->input->post('prev_vec_route');
            $pre_route_id   = $this->input->post('pre_route_id');
            $route_id       = $this->input->post('route_id');
            $driver_id      = $this->input->post('driver_id');
            $attender_id    = $this->_resolve_attender_id($this->input->post('attender_id'));

            $add_result    = array_diff($vehicle, $prev_vec_route);
            $delete_result = array_diff($prev_vec_route, $vehicle);

            if ($pre_route_id != $route_id) {
                $this->vehroute_model->removeByroute($pre_route_id);
                $vehicle_batch_array = array();
                foreach ($vehicle as $vec_key => $vec_value) {

                    $vehicle_array = array(
                        'route_id'    => $route_id,
                        'vehicle_id'  => $vec_value,
                        'driver_id'   => ($driver_id != '') ? $driver_id : null,
                        'attender_id' => ($attender_id != '') ? $attender_id : null,
                    );

                    $vehicle_batch_array[] = $vehicle_array;
                }

                $this->vehroute_model->add($vehicle_batch_array);
            } else {
                // Update driver/attender for all records in this route
                $this->vehroute_model->updateDriverAttender($pre_route_id, $driver_id, $attender_id);

                if (!empty($add_result)) {
                    $vehicle_batch_array = array();
                    foreach ($add_result as $vec_add_key => $vec_add_value) {

                        $vehicle_array = array(
                            'route_id'    => $pre_route_id,
                            'vehicle_id'  => $vec_add_value,
                            'driver_id'   => ($driver_id != '') ? $driver_id : null,
                            'attender_id' => ($attender_id != '') ? $attender_id : null,
                        );

                        $vehicle_batch_array[] = $vehicle_array;
                    }
                    $this->vehroute_model->add($vehicle_batch_array);
                }

                if (!empty($delete_result)) {
                    $vehicle_delete_array = array();
                    foreach ($delete_result as $vec_delete_key => $vec_delete_value) {
                        $vehicle_delete_array[] = $vec_delete_value;
                    }

                    $this->vehroute_model->remove($pre_route_id, $vehicle_delete_array);
                }
            }

            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/vehroute/index');
        }
    }

    /**
     * Resolve synthetic staff attender IDs (e.g. "staff_5") into a valid integer attenders.id
     */
    private function _resolve_attender_id($attender_id)
    {
        if ($attender_id === '' || $attender_id === null) {
            return null;
        }
        if (is_string($attender_id) && strpos($attender_id, 'staff_') === 0) {
            $staff_id = (int)str_replace('staff_', '', $attender_id);
            $staff    = $this->db->where('id', $staff_id)->get('staff')->row_array();
            if (!$staff) {
                return null;
            }
            $name_first = trim($staff['name']);
            $full_name  = trim($staff['name'] . ' ' . $staff['surname']);

            $existing = $this->db->group_start()
                ->where('attender_name', $full_name)
                ->or_where('attender_name', $name_first)
                ->group_end()
                ->limit(1)
                ->get('attenders')->row_array();

            if ($existing) {
                return (int)$existing['id'];
            }

            $new_id = $this->attender_model->add(array(
                'attender_name' => $name_first ?: $full_name,
                'address'       => !empty($staff['local_address']) ? $staff['local_address'] : '-',
                'note'          => 'Staff ID: ' . $staff_id,
                'status'        => ($staff['is_active'] == 1) ? 'Active' : 'Inactive',
            ));
            return $new_id ? (int)$new_id : null;
        }
        return (int)$attender_id;
    }

}
