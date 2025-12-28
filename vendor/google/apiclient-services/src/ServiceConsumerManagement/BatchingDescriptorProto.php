<?php


namespace Google\Service\ServiceConsumerManagement;

class BatchingDescriptorProto extends \Google\Collection
{
  protected $collection_key = 'discriminatorFields';
  
  public $batchedField;
  
  public $discriminatorFields;
  
  public $subresponseField;

  
  public function setBatchedField($batchedField)
  {
    $this->batchedField = $batchedField;
  }
  
  public function getBatchedField()
  {
    return $this->batchedField;
  }
  
  public function setDiscriminatorFields($discriminatorFields)
  {
    $this->discriminatorFields = $discriminatorFields;
  }
  
  public function getDiscriminatorFields()
  {
    return $this->discriminatorFields;
  }
  
  public function setSubresponseField($subresponseField)
  {
    $this->subresponseField = $subresponseField;
  }
  
  public function getSubresponseField()
  {
    return $this->subresponseField;
  }
}


class_alias(BatchingDescriptorProto::class, 'Google_Service_ServiceConsumerManagement_BatchingDescriptorProto');
