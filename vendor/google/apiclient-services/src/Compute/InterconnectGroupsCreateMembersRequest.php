<?php


namespace Google\Service\Compute;

class InterconnectGroupsCreateMembersRequest extends \Google\Model
{
  protected $requestType = InterconnectGroupsCreateMembers::class;
  protected $requestDataType = '';

  
  public function setRequest(InterconnectGroupsCreateMembers $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
}


class_alias(InterconnectGroupsCreateMembersRequest::class, 'Google_Service_Compute_InterconnectGroupsCreateMembersRequest');
