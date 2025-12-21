<?php


namespace Google\Service\Dataform;

class NotebookRuntimeOptions extends \Google\Model
{
  
  public $aiPlatformNotebookRuntimeTemplate;
  
  public $gcsOutputBucket;

  
  public function setAiPlatformNotebookRuntimeTemplate($aiPlatformNotebookRuntimeTemplate)
  {
    $this->aiPlatformNotebookRuntimeTemplate = $aiPlatformNotebookRuntimeTemplate;
  }
  
  public function getAiPlatformNotebookRuntimeTemplate()
  {
    return $this->aiPlatformNotebookRuntimeTemplate;
  }
  
  public function setGcsOutputBucket($gcsOutputBucket)
  {
    $this->gcsOutputBucket = $gcsOutputBucket;
  }
  
  public function getGcsOutputBucket()
  {
    return $this->gcsOutputBucket;
  }
}


class_alias(NotebookRuntimeOptions::class, 'Google_Service_Dataform_NotebookRuntimeOptions');
