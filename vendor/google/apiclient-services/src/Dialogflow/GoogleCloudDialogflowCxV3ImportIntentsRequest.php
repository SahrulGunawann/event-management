<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ImportIntentsRequest extends \Google\Model
{
  
  public const MERGE_OPTION_MERGE_OPTION_UNSPECIFIED = 'MERGE_OPTION_UNSPECIFIED';
  
  public const MERGE_OPTION_REJECT = 'REJECT';
  
  public const MERGE_OPTION_REPLACE = 'REPLACE';
  
  public const MERGE_OPTION_MERGE = 'MERGE';
  
  public const MERGE_OPTION_RENAME = 'RENAME';
  
  public const MERGE_OPTION_REPORT_CONFLICT = 'REPORT_CONFLICT';
  
  public const MERGE_OPTION_KEEP = 'KEEP';
  protected $intentsContentType = GoogleCloudDialogflowCxV3InlineSource::class;
  protected $intentsContentDataType = '';
  
  public $intentsUri;
  
  public $mergeOption;

  
  public function setIntentsContent(GoogleCloudDialogflowCxV3InlineSource $intentsContent)
  {
    $this->intentsContent = $intentsContent;
  }
  
  public function getIntentsContent()
  {
    return $this->intentsContent;
  }
  
  public function setIntentsUri($intentsUri)
  {
    $this->intentsUri = $intentsUri;
  }
  
  public function getIntentsUri()
  {
    return $this->intentsUri;
  }
  
  public function setMergeOption($mergeOption)
  {
    $this->mergeOption = $mergeOption;
  }
  
  public function getMergeOption()
  {
    return $this->mergeOption;
  }
}


class_alias(GoogleCloudDialogflowCxV3ImportIntentsRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ImportIntentsRequest');
