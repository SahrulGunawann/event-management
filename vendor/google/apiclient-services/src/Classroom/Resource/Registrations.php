<?php


namespace Google\Service\Classroom\Resource;

use Google\Service\Classroom\ClassroomEmpty;
use Google\Service\Classroom\Registration;


class Registrations extends \Google\Service\Resource
{
  
  public function create(Registration $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Registration::class);
  }
  
  public function delete($registrationId, $optParams = [])
  {
    $params = ['registrationId' => $registrationId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ClassroomEmpty::class);
  }
}


class_alias(Registrations::class, 'Google_Service_Classroom_Resource_Registrations');
