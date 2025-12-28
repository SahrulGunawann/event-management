<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ImportEntityTypesRequest extends \Google\Model
{
  
  public const MERGE_OPTION_MERGE_OPTION_UNSPECIFIED = 'MERGE_OPTION_UNSPECIFIED';
  
  public const MERGE_OPTION_REPLACE = 'REPLACE';
  
  public const MERGE_OPTION_MERGE = 'MERGE';
  
  public const MERGE_OPTION_RENAME = 'RENAME';
  
  public const MERGE_OPTION_REPORT_CONFLICT = 'REPORT_CONFLICT';
  
  public const MERGE_OPTION_KEEP = 'KEEP';
  protected $entityTypesContentType = GoogleCloudDialogflowCxV3InlineSource::class;
  protected $entityTypesContentDataType = '';
  
  public $entityTypesUri;
  
  public $mergeOption;
  
  public $targetEntityType;

  
  public function setEntityTypesContent(GoogleCloudDialogflowCxV3InlineSource $entityTypesContent)
  {
    $this->entityTypesContent = $entityTypesContent;
  }
  
  public function getEntityTypesContent()
  {
    return $this->entityTypesContent;
  }
  
  public function setEntityTypesUri($entityTypesUri)
  {
    $this->entityTypesUri = $entityTypesUri;
  }
  
  public function getEntityTypesUri()
  {
    return $this->entityTypesUri;
  }
  
  public function setMergeOption($mergeOption)
  {
    $this->mergeOption = $mergeOption;
  }
  
  public function getMergeOption()
  {
    return $this->mergeOption;
  }
  
  public function setTargetEntityType($targetEntityType)
  {
    $this->targetEntityType = $targetEntityType;
  }
  
  public function getTargetEntityType()
  {
    return $this->targetEntityType;
  }
}


class_alias(GoogleCloudDialogflowCxV3ImportEntityTypesRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ImportEntityTypesRequest');
