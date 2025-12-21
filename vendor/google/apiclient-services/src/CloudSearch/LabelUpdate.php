<?php


namespace Google\Service\CloudSearch;

class LabelUpdate extends \Google\Model
{
  
  public $canonicalName;
  protected $labelCreatedType = LabelCreated::class;
  protected $labelCreatedDataType = '';
  protected $labelDeletedType = LabelDeleted::class;
  protected $labelDeletedDataType = '';
  
  public $labelId;
  protected $labelRenamedType = LabelRenamed::class;
  protected $labelRenamedDataType = '';
  protected $labelUpdatedType = LabelUpdated::class;
  protected $labelUpdatedDataType = '';
  
  public $syncId;

  
  public function setCanonicalName($canonicalName)
  {
    $this->canonicalName = $canonicalName;
  }
  
  public function getCanonicalName()
  {
    return $this->canonicalName;
  }
  
  public function setLabelCreated(LabelCreated $labelCreated)
  {
    $this->labelCreated = $labelCreated;
  }
  
  public function getLabelCreated()
  {
    return $this->labelCreated;
  }
  
  public function setLabelDeleted(LabelDeleted $labelDeleted)
  {
    $this->labelDeleted = $labelDeleted;
  }
  
  public function getLabelDeleted()
  {
    return $this->labelDeleted;
  }
  
  public function setLabelId($labelId)
  {
    $this->labelId = $labelId;
  }
  
  public function getLabelId()
  {
    return $this->labelId;
  }
  
  public function setLabelRenamed(LabelRenamed $labelRenamed)
  {
    $this->labelRenamed = $labelRenamed;
  }
  
  public function getLabelRenamed()
  {
    return $this->labelRenamed;
  }
  
  public function setLabelUpdated(LabelUpdated $labelUpdated)
  {
    $this->labelUpdated = $labelUpdated;
  }
  
  public function getLabelUpdated()
  {
    return $this->labelUpdated;
  }
  
  public function setSyncId($syncId)
  {
    $this->syncId = $syncId;
  }
  
  public function getSyncId()
  {
    return $this->syncId;
  }
}


class_alias(LabelUpdate::class, 'Google_Service_CloudSearch_LabelUpdate');
