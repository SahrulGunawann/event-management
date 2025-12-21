<?php


namespace Google\Service\Storagetransfer;

class AzureCredentials extends \Google\Model
{
  
  public $sasToken;

  
  public function setSasToken($sasToken)
  {
    $this->sasToken = $sasToken;
  }
  
  public function getSasToken()
  {
    return $this->sasToken;
  }
}


class_alias(AzureCredentials::class, 'Google_Service_Storagetransfer_AzureCredentials');
