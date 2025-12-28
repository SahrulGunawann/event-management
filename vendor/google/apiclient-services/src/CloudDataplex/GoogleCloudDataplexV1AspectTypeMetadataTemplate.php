<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1AspectTypeMetadataTemplate extends \Google\Collection
{
  protected $collection_key = 'recordFields';
  protected $annotationsType = GoogleCloudDataplexV1AspectTypeMetadataTemplateAnnotations::class;
  protected $annotationsDataType = '';
  protected $arrayItemsType = GoogleCloudDataplexV1AspectTypeMetadataTemplate::class;
  protected $arrayItemsDataType = '';
  protected $constraintsType = GoogleCloudDataplexV1AspectTypeMetadataTemplateConstraints::class;
  protected $constraintsDataType = '';
  protected $enumValuesType = GoogleCloudDataplexV1AspectTypeMetadataTemplateEnumValue::class;
  protected $enumValuesDataType = 'array';
  
  public $index;
  protected $mapItemsType = GoogleCloudDataplexV1AspectTypeMetadataTemplate::class;
  protected $mapItemsDataType = '';
  
  public $name;
  protected $recordFieldsType = GoogleCloudDataplexV1AspectTypeMetadataTemplate::class;
  protected $recordFieldsDataType = 'array';
  
  public $type;
  
  public $typeId;
  
  public $typeRef;

  
  public function setAnnotations(GoogleCloudDataplexV1AspectTypeMetadataTemplateAnnotations $annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setArrayItems(GoogleCloudDataplexV1AspectTypeMetadataTemplate $arrayItems)
  {
    $this->arrayItems = $arrayItems;
  }
  
  public function getArrayItems()
  {
    return $this->arrayItems;
  }
  
  public function setConstraints(GoogleCloudDataplexV1AspectTypeMetadataTemplateConstraints $constraints)
  {
    $this->constraints = $constraints;
  }
  
  public function getConstraints()
  {
    return $this->constraints;
  }
  
  public function setEnumValues($enumValues)
  {
    $this->enumValues = $enumValues;
  }
  
  public function getEnumValues()
  {
    return $this->enumValues;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setMapItems(GoogleCloudDataplexV1AspectTypeMetadataTemplate $mapItems)
  {
    $this->mapItems = $mapItems;
  }
  
  public function getMapItems()
  {
    return $this->mapItems;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRecordFields($recordFields)
  {
    $this->recordFields = $recordFields;
  }
  
  public function getRecordFields()
  {
    return $this->recordFields;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setTypeId($typeId)
  {
    $this->typeId = $typeId;
  }
  
  public function getTypeId()
  {
    return $this->typeId;
  }
  
  public function setTypeRef($typeRef)
  {
    $this->typeRef = $typeRef;
  }
  
  public function getTypeRef()
  {
    return $this->typeRef;
  }
}


class_alias(GoogleCloudDataplexV1AspectTypeMetadataTemplate::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1AspectTypeMetadataTemplate');
