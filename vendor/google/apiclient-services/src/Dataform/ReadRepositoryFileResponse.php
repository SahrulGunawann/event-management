<?php


namespace Google\Service\Dataform;

class ReadRepositoryFileResponse extends \Google\Model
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


class_alias(ReadRepositoryFileResponse::class, 'Google_Service_Dataform_ReadRepositoryFileResponse');
