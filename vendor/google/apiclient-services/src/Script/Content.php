<?php


namespace Google\Service\Script;

class Content extends \Google\Collection
{
  protected $collection_key = 'files';
  protected $filesType = ScriptFile::class;
  protected $filesDataType = 'array';
  
  public $scriptId;

  
  public function setFiles($files)
  {
    $this->files = $files;
  }
  
  public function getFiles()
  {
    return $this->files;
  }
  
  public function setScriptId($scriptId)
  {
    $this->scriptId = $scriptId;
  }
  
  public function getScriptId()
  {
    return $this->scriptId;
  }
}


class_alias(Content::class, 'Google_Service_Script_Content');
