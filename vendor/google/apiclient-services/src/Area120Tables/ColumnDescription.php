<?php


namespace Google\Service\Area120Tables;

class ColumnDescription extends \Google\Collection
{
  protected $collection_key = 'labels';
  
  public $dataType;
  protected $dateDetailsType = DateDetails::class;
  protected $dateDetailsDataType = '';
  
  public $id;
  protected $labelsType = LabeledItem::class;
  protected $labelsDataType = 'array';
  protected $lookupDetailsType = LookupDetails::class;
  protected $lookupDetailsDataType = '';
  
  public $multipleValuesDisallowed;
  
  public $name;
  
  public $readonly;
  protected $relationshipDetailsType = RelationshipDetails::class;
  protected $relationshipDetailsDataType = '';

  
  public function setDataType($dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
  public function setDateDetails(DateDetails $dateDetails)
  {
    $this->dateDetails = $dateDetails;
  }
  
  public function getDateDetails()
  {
    return $this->dateDetails;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLookupDetails(LookupDetails $lookupDetails)
  {
    $this->lookupDetails = $lookupDetails;
  }
  
  public function getLookupDetails()
  {
    return $this->lookupDetails;
  }
  
  public function setMultipleValuesDisallowed($multipleValuesDisallowed)
  {
    $this->multipleValuesDisallowed = $multipleValuesDisallowed;
  }
  
  public function getMultipleValuesDisallowed()
  {
    return $this->multipleValuesDisallowed;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReadonly($readonly)
  {
    $this->readonly = $readonly;
  }
  
  public function getReadonly()
  {
    return $this->readonly;
  }
  
  public function setRelationshipDetails(RelationshipDetails $relationshipDetails)
  {
    $this->relationshipDetails = $relationshipDetails;
  }
  
  public function getRelationshipDetails()
  {
    return $this->relationshipDetails;
  }
}


class_alias(ColumnDescription::class, 'Google_Service_Area120Tables_ColumnDescription');
