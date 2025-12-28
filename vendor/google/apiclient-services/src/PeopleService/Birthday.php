<?php


namespace Google\Service\PeopleService;

class Birthday extends \Google\Model
{
  protected $dateType = Date::class;
  protected $dateDataType = '';
  protected $metadataType = FieldMetadata::class;
  protected $metadataDataType = '';
  
  public $text;

  
  public function setDate(Date $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  
  public function setMetadata(FieldMetadata $metadata)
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


class_alias(Birthday::class, 'Google_Service_PeopleService_Birthday');
