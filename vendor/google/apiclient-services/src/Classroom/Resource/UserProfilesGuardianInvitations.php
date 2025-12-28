<?php


namespace Google\Service\Classroom\Resource;

use Google\Service\Classroom\GuardianInvitation;
use Google\Service\Classroom\ListGuardianInvitationsResponse;


class UserProfilesGuardianInvitations extends \Google\Service\Resource
{
  
  public function create($studentId, GuardianInvitation $postBody, $optParams = [])
  {
    $params = ['studentId' => $studentId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GuardianInvitation::class);
  }
  
  public function get($studentId, $invitationId, $optParams = [])
  {
    $params = ['studentId' => $studentId, 'invitationId' => $invitationId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GuardianInvitation::class);
  }
  
  public function listUserProfilesGuardianInvitations($studentId, $optParams = [])
  {
    $params = ['studentId' => $studentId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListGuardianInvitationsResponse::class);
  }
  
  public function patch($studentId, $invitationId, GuardianInvitation $postBody, $optParams = [])
  {
    $params = ['studentId' => $studentId, 'invitationId' => $invitationId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GuardianInvitation::class);
  }
}


class_alias(UserProfilesGuardianInvitations::class, 'Google_Service_Classroom_Resource_UserProfilesGuardianInvitations');
