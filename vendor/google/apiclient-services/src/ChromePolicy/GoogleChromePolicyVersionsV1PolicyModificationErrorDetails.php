<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyVersionsV1PolicyModificationErrorDetails extends \Google\Collection
{
  protected $collection_key = 'modificationErrors';
  protected $modificationErrorsType = GoogleChromePolicyVersionsV1PolicyModificationError::class;
  protected $modificationErrorsDataType = 'array';

  
  public function setModificationErrors($modificationErrors)
  {
    $this->modificationErrors = $modificationErrors;
  }
  
  public function getModificationErrors()
  {
    return $this->modificationErrors;
  }
}


class_alias(GoogleChromePolicyVersionsV1PolicyModificationErrorDetails::class, 'Google_Service_ChromePolicy_GoogleChromePolicyVersionsV1PolicyModificationErrorDetails');
