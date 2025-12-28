<?php


namespace Google\Service\Dataform;

class WriteFile extends \Google\Model
{
  
  public $contents;

  
  public function setContents($contents)
  {
    $this->contents = $contents;
  }
  
  public function getContents()
  {
    return $this->contents;
  }
}


class_alias(WriteFile::class, 'Google_Service_Dataform_WriteFile');
