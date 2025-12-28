<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1MergeFieldsOptions extends \Google\Model
{
  
  public $replaceMessageFields;
  
  public $replaceRepeatedFields;

  
  public function setReplaceMessageFields($replaceMessageFields)
  {
    $this->replaceMessageFields = $replaceMessageFields;
  }
  
  public function getReplaceMessageFields()
  {
    return $this->replaceMessageFields;
  }
  
  public function setReplaceRepeatedFields($replaceRepeatedFields)
  {
    $this->replaceRepeatedFields = $replaceRepeatedFields;
  }
  
  public function getReplaceRepeatedFields()
  {
    return $this->replaceRepeatedFields;
  }
}


class_alias(GoogleCloudContentwarehouseV1MergeFieldsOptions::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1MergeFieldsOptions');
