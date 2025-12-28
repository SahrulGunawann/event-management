<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1InitializeEncryptionSpecRequest extends \Google\Model
{
  protected $encryptionSpecType = GoogleCloudContactcenterinsightsV1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';

  
  public function setEncryptionSpec(GoogleCloudContactcenterinsightsV1EncryptionSpec $encryptionSpec)
  {
    $this->encryptionSpec = $encryptionSpec;
  }
  
  public function getEncryptionSpec()
  {
    return $this->encryptionSpec;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1InitializeEncryptionSpecRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1InitializeEncryptionSpecRequest');
