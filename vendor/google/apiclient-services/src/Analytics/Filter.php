<?php


namespace Google\Service\Analytics;

class Filter extends \Google\Model
{
  
  public $accountId;
  protected $advancedDetailsType = FilterAdvancedDetails::class;
  protected $advancedDetailsDataType = '';
  
  public $created;
  protected $excludeDetailsType = FilterExpression::class;
  protected $excludeDetailsDataType = '';
  
  public $id;
  protected $includeDetailsType = FilterExpression::class;
  protected $includeDetailsDataType = '';
  
  public $kind;
  protected $lowercaseDetailsType = FilterLowercaseDetails::class;
  protected $lowercaseDetailsDataType = '';
  
  public $name;
  protected $parentLinkType = FilterParentLink::class;
  protected $parentLinkDataType = '';
  protected $searchAndReplaceDetailsType = FilterSearchAndReplaceDetails::class;
  protected $searchAndReplaceDetailsDataType = '';
  
  public $selfLink;
  
  public $type;
  
  public $updated;
  protected $uppercaseDetailsType = FilterUppercaseDetails::class;
  protected $uppercaseDetailsDataType = '';

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setAdvancedDetails(FilterAdvancedDetails $advancedDetails)
  {
    $this->advancedDetails = $advancedDetails;
  }
  
  public function getAdvancedDetails()
  {
    return $this->advancedDetails;
  }
  
  public function setCreated($created)
  {
    $this->created = $created;
  }
  
  public function getCreated()
  {
    return $this->created;
  }
  
  public function setExcludeDetails(FilterExpression $excludeDetails)
  {
    $this->excludeDetails = $excludeDetails;
  }
  
  public function getExcludeDetails()
  {
    return $this->excludeDetails;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIncludeDetails(FilterExpression $includeDetails)
  {
    $this->includeDetails = $includeDetails;
  }
  
  public function getIncludeDetails()
  {
    return $this->includeDetails;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLowercaseDetails(FilterLowercaseDetails $lowercaseDetails)
  {
    $this->lowercaseDetails = $lowercaseDetails;
  }
  
  public function getLowercaseDetails()
  {
    return $this->lowercaseDetails;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParentLink(FilterParentLink $parentLink)
  {
    $this->parentLink = $parentLink;
  }
  
  public function getParentLink()
  {
    return $this->parentLink;
  }
  
  public function setSearchAndReplaceDetails(FilterSearchAndReplaceDetails $searchAndReplaceDetails)
  {
    $this->searchAndReplaceDetails = $searchAndReplaceDetails;
  }
  
  public function getSearchAndReplaceDetails()
  {
    return $this->searchAndReplaceDetails;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUpdated($updated)
  {
    $this->updated = $updated;
  }
  
  public function getUpdated()
  {
    return $this->updated;
  }
  
  public function setUppercaseDetails(FilterUppercaseDetails $uppercaseDetails)
  {
    $this->uppercaseDetails = $uppercaseDetails;
  }
  
  public function getUppercaseDetails()
  {
    return $this->uppercaseDetails;
  }
}


class_alias(Filter::class, 'Google_Service_Analytics_Filter');
