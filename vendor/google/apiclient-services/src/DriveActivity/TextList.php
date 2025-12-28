<?php


namespace Google\Service\DriveActivity;

class TextList extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = Text::class;
  protected $valuesDataType = 'array';

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(TextList::class, 'Google_Service_DriveActivity_TextList');
