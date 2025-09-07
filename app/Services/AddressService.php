<?php

namespace App\Services;

use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Services\Common\BaseService;
use Illuminate\Support\Facades\DB;

/**
 * Class JsonResponseService
 * @package App\Services
 */
class AddressService extends BaseService
{

    public function countries()
    {
        $countries = Country::orderBy('name', 'asc')
            ->get();
        return $countries;
    }

    public function states($country_id)
    {
        $states = State::where('country_id', $country_id)->orderBy('name', 'asc')
            ->get();
        return $states;
    }

    public function cities($state_id)
    {
        $cities = City::where('state_id', $state_id)->orderBy('name', 'asc')
            ->get();
        return $cities;
    }

}
