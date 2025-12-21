<?php


namespace Google\Service\CloudTalentSolution;

class ListCompaniesResponse extends \Google\Collection
{
  protected $collection_key = 'companies';
  protected $companiesType = Company::class;
  protected $companiesDataType = 'array';
  protected $metadataType = ResponseMetadata::class;
  protected $metadataDataType = '';
  
  public $nextPageToken;

  
  public function setCompanies($companies)
  {
    $this->companies = $companies;
  }
  
  public function getCompanies()
  {
    return $this->companies;
  }
  
  public function setMetadata(ResponseMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListCompaniesResponse::class, 'Google_Service_CloudTalentSolution_ListCompaniesResponse');
