<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1Instruction extends \Google\Collection
{
  
  public const DATA_TYPE_DATA_TYPE_UNSPECIFIED = 'DATA_TYPE_UNSPECIFIED';
  
  public const DATA_TYPE_IMAGE = 'IMAGE';
  
  public const DATA_TYPE_VIDEO = 'VIDEO';
  
  public const DATA_TYPE_TEXT = 'TEXT';
  
  public const DATA_TYPE_GENERAL_DATA = 'GENERAL_DATA';
  protected $collection_key = 'blockingResources';
  
  public $blockingResources;
  
  public $createTime;
  protected $csvInstructionType = GoogleCloudDatalabelingV1beta1CsvInstruction::class;
  protected $csvInstructionDataType = '';
  
  public $dataType;
  
  public $description;
  
  public $displayName;
  
  public $name;
  protected $pdfInstructionType = GoogleCloudDatalabelingV1beta1PdfInstruction::class;
  protected $pdfInstructionDataType = '';
  
  public $updateTime;

  
  public function setBlockingResources($blockingResources)
  {
    $this->blockingResources = $blockingResources;
  }
  
  public function getBlockingResources()
  {
    return $this->blockingResources;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCsvInstruction(GoogleCloudDatalabelingV1beta1CsvInstruction $csvInstruction)
  {
    $this->csvInstruction = $csvInstruction;
  }
  
  public function getCsvInstruction()
  {
    return $this->csvInstruction;
  }
  
  public function setDataType($dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPdfInstruction(GoogleCloudDatalabelingV1beta1PdfInstruction $pdfInstruction)
  {
    $this->pdfInstruction = $pdfInstruction;
  }
  
  public function getPdfInstruction()
  {
    return $this->pdfInstruction;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1Instruction::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1Instruction');
