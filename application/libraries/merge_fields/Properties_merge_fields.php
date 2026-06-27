<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Properties_merge_fields extends App_merge_fields
{
    public function build()
    {
        return [
            [
                'name'      => 'Property Name',
                'key'       => '{property_name}',
                'available' => [
                    'properties',
                ],
            ],
            [
                'name'      => 'Property Reference',
                'key'       => '{property_reference}',
                'available' => [
                    'properties',
                ],
            ],
            [
                'name'      => 'Property Type',
                'key'       => '{property_type}',
                'available' => [
                    'properties',
                ],
            ],
            [
                'name'      => 'Property Location',
                'key'       => '{property_location}',
                'available' => [
                    'properties',
                ],
            ],
            [
                'name'      => 'Property Price',
                'key'       => '{property_price}',
                'available' => [
                    'properties',
                ],
            ],
            [
                'name'      => 'Property Area',
                'key'       => '{property_area}',
                'available' => [
                    'properties',
                ],
            ],
            [
                'name'      => 'Property Purpose',
                'key'       => '{property_purpose}',
                'available' => [
                    'properties',
                ],
            ],
            [
                'name'      => 'Property Developer',
                'key'       => '{property_developer}',
                'available' => [
                    'properties',
                ],
            ],
            [
                'name'      => 'Property Unit Type',
                'key'       => '{property_unit_type}',
                'available' => [
                    'properties',
                ],
            ],
            [
                'name'      => 'Property Status',
                'key'       => '{property_status}',
                'available' => [
                    'properties',
                ],
            ],
            [
                'name'      => 'Property Bedrooms',
                'key'       => '{property_bedrooms}',
                'available' => [
                    'properties',
                ],
            ],
            [
                'name'      => 'Property Bathrooms',
                'key'       => '{property_bathrooms}',
                'available' => [
                    'properties',
                ],
            ],
            [
                'name'      => 'Property Handover Date',
                'key'       => '{property_handover_date}',
                'available' => [
                    'properties',
                ],
            ],
            [
                'name'      => 'Property Link',
                'key'       => '{property_link}',
                'available' => [
                    'properties',
                ],
            ],
            [
                'name'      => 'Client Name',
                'key'       => '{client_name}',
                'available' => [
                    'properties',
                ],
            ],
        ];
    }

    /**
     * Property merge fields
     * @param  mixed $id property id
     * @return array
     */
    public function format($id)
    {
        $fields = [];

        $fields['{property_name}']          = '';
        $fields['{property_reference}']     = '';
        $fields['{property_type}']          = '';
        $fields['{property_location}']      = '';
        $fields['{property_price}']         = '';
        $fields['{property_area}']          = '';
        $fields['{property_purpose}']       = '';
        $fields['{property_developer}']     = '';
        $fields['{property_unit_type}']     = '';
        $fields['{property_status}']        = '';
        $fields['{property_bedrooms}']      = '';
        $fields['{property_bathrooms}']     = '';
        $fields['{property_handover_date}'] = '';
        $fields['{property_link}']          = '';
        $fields['{client_name}']            = '';

        if (is_numeric($id)) {
            $this->ci->db->where('id', $id);
            $property = $this->ci->db->get(db_prefix().'properties')->row();
        } else {
            $property = $id;
        }

        if (!$property) {
            return $fields;
        }

        $fields['{property_name}']          = $property->project_name ?: '';
        $fields['{property_reference}']     = $property->property_reference ?: '';
        $fields['{property_type}']          = $property->property_type ?: '';
        $fields['{property_location}']      = $property->location ?: '';
        $fields['{property_price}']         = $property->price ? app_format_money($property->price, get_base_currency()) : '';
        $fields['{property_area}']          = $property->area ? $property->area . ' sq ft' : '';
        $fields['{property_purpose}']       = $property->purpose ?: '';
        $fields['{property_developer}']     = $property->developer ?: '';
        $fields['{property_unit_type}']     = $property->unit_type ?: '';
        $fields['{property_status}']        = $property->property_status ?: '';
        $fields['{property_bedrooms}']      = $property->bedrooms ?: '';
        $fields['{property_bathrooms}']     = $property->bathrooms ?: '';
        $fields['{property_handover_date}'] = $property->handover_date ? _d($property->handover_date) : '';
        $fields['{property_link}']          = admin_url('properties/load_project/' . $property->id);

        // Client name will be populated from email recipient
        $fields['{client_name}']            = '';

        return hooks()->apply_filters('properties_merge_fields', $fields, [
            'id'       => $id,
            'property' => $property,
        ]);
    }
}
