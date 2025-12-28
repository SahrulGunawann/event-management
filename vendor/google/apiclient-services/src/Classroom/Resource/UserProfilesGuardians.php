<?php


namespace Google\Service\Classroom\Resource;

use Google\Service\Classroom\ClassroomEmpty;
use Google\Service\Classroom\Guardian;
use Google\Service\Classroom\ListGuardiansResponse;


class UserProfilesGuardians extends \Google\Service\Resource
{
  
  public function delete($studentId, $guardianId, $optParams = [])
  {
    $params = ['studentId' => $studentId, 'guardianId' => $guardianId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ClassroomEmpty::class);
  }
  
  public function get($studentId, $guardianId, $optParams = [])
  {
    $params = ['studentId' => $studentId, 'guardianId' => $guardianId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Guardian::class);
  }
  
  public function listUserProfilesGuardians($studentId, $optParams = [])
  {
    $params = ['studentId' => $studentId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListGuardiansResponse::class);
  }
}


class_alias(UserProfilesGuardians::class, 'Google_Service_Classroom_Resource_UserProfilesGuardians');
