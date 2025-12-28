<?php


namespace Google\Service\NetworkManagement;

class ServerlessExternalConnectionInfo extends \Google\Model
{
  
  public $selectedIpAddress;

  
  public function setSelectedIpAddress($selectedIpAddress)
  {
    $this->selectedIpAddress = $selectedIpAddress;
  }
  
  public function getSelectedIpAddress()
  {
    return $this->selectedIpAddress;
  }
}


class_alias(ServerlessExternalConnectionInfo::class, 'Google_Service_NetworkManagement_ServerlessExternalConnectionInfo');
