<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV1alphaErrorDetails extends \Google\Model
{
  
  public $details;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
}


class_alias(GoogleCloudMetastoreV1alphaErrorDetails::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV1alphaErrorDetails');
