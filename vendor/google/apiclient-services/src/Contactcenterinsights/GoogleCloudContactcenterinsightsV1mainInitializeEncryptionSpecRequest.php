<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainInitializeEncryptionSpecRequest extends \Google\Model
{
  protected $encryptionSpecType = GoogleCloudContactcenterinsightsV1mainEncryptionSpec::class;
  protected $encryptionSpecDataType = '';

  
  public function setEncryptionSpec(GoogleCloudContactcenterinsightsV1mainEncryptionSpec $encryptionSpec)
  {
    $this->encryptionSpec = $encryptionSpec;
  }
  
  public function getEncryptionSpec()
  {
    return $this->encryptionSpec;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainInitializeEncryptionSpecRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainInitializeEncryptionSpecRequest');
