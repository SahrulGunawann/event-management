<?php


namespace Google\Service\Sheets;

class ProtectedRange extends \Google\Collection
{
  protected $collection_key = 'unprotectedRanges';
  
  public $description;
  protected $editorsType = Editors::class;
  protected $editorsDataType = '';
  
  public $namedRangeId;
  
  public $protectedRangeId;
  protected $rangeType = GridRange::class;
  protected $rangeDataType = '';
  
  public $requestingUserCanEdit;
  
  public $tableId;
  protected $unprotectedRangesType = GridRange::class;
  protected $unprotectedRangesDataType = 'array';
  
  public $warningOnly;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEditors(Editors $editors)
  {
    $this->editors = $editors;
  }
  
  public function getEditors()
  {
    return $this->editors;
  }
  
  public function setNamedRangeId($namedRangeId)
  {
    $this->namedRangeId = $namedRangeId;
  }
  
  public function getNamedRangeId()
  {
    return $this->namedRangeId;
  }
  
  public function setProtectedRangeId($protectedRangeId)
  {
    $this->protectedRangeId = $protectedRangeId;
  }
  
  public function getProtectedRangeId()
  {
    return $this->protectedRangeId;
  }
  
  public function setRange(GridRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
  
  public function setRequestingUserCanEdit($requestingUserCanEdit)
  {
    $this->requestingUserCanEdit = $requestingUserCanEdit;
  }
  
  public function getRequestingUserCanEdit()
  {
    return $this->requestingUserCanEdit;
  }
  
  public function setTableId($tableId)
  {
    $this->tableId = $tableId;
  }
  
  public function getTableId()
  {
    return $this->tableId;
  }
  
  public function setUnprotectedRanges($unprotectedRanges)
  {
    $this->unprotectedRanges = $unprotectedRanges;
  }
  
  public function getUnprotectedRanges()
  {
    return $this->unprotectedRanges;
  }
  
  public function setWarningOnly($warningOnly)
  {
    $this->warningOnly = $warningOnly;
  }
  
  public function getWarningOnly()
  {
    return $this->warningOnly;
  }
}


class_alias(ProtectedRange::class, 'Google_Service_Sheets_ProtectedRange');
