<?php


namespace Google\Service\Bigquery;

class RowAccessPolicy extends \Google\Collection
{
  protected $collection_key = 'grantees';
  
  public $creationTime;
  
  public $etag;
  
  public $filterPredicate;
  
  public $grantees;
  
  public $lastModifiedTime;
  protected $rowAccessPolicyReferenceType = RowAccessPolicyReference::class;
  protected $rowAccessPolicyReferenceDataType = '';

  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setFilterPredicate($filterPredicate)
  {
    $this->filterPredicate = $filterPredicate;
  }
  
  public function getFilterPredicate()
  {
    return $this->filterPredicate;
  }
  
  public function setGrantees($grantees)
  {
    $this->grantees = $grantees;
  }
  
  public function getGrantees()
  {
    return $this->grantees;
  }
  
  public function setLastModifiedTime($lastModifiedTime)
  {
    $this->lastModifiedTime = $lastModifiedTime;
  }
  
  public function getLastModifiedTime()
  {
    return $this->lastModifiedTime;
  }
  
  public function setRowAccessPolicyReference(RowAccessPolicyReference $rowAccessPolicyReference)
  {
    $this->rowAccessPolicyReference = $rowAccessPolicyReference;
  }
  
  public function getRowAccessPolicyReference()
  {
    return $this->rowAccessPolicyReference;
  }
}


class_alias(RowAccessPolicy::class, 'Google_Service_Bigquery_RowAccessPolicy');
