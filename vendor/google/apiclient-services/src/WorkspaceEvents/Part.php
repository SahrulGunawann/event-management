<?php


namespace Google\Service\WorkspaceEvents;

class Part extends \Google\Model
{
  protected $dataType = DataPart::class;
  protected $dataDataType = '';
  protected $fileType = FilePart::class;
  protected $fileDataType = '';
  
  public $metadata;
  
  public $text;

  
  public function setData(DataPart $data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setFile(FilePart $file)
  {
    $this->file = $file;
  }
  
  public function getFile()
  {
    return $this->file;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(Part::class, 'Google_Service_WorkspaceEvents_Part');
