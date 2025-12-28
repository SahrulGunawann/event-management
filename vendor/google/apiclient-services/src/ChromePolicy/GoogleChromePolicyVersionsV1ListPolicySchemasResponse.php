<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyVersionsV1ListPolicySchemasResponse extends \Google\Collection
{
  protected $collection_key = 'policySchemas';
  
  public $nextPageToken;
  protected $policySchemasType = GoogleChromePolicyVersionsV1PolicySchema::class;
  protected $policySchemasDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPolicySchemas($policySchemas)
  {
    $this->policySchemas = $policySchemas;
  }
  
  public function getPolicySchemas()
  {
    return $this->policySchemas;
  }
}


class_alias(GoogleChromePolicyVersionsV1ListPolicySchemasResponse::class, 'Google_Service_ChromePolicy_GoogleChromePolicyVersionsV1ListPolicySchemasResponse');
