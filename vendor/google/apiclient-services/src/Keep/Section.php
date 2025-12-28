<?php


namespace Google\Service\Keep;

class Section extends \Google\Model
{
  protected $listType = ListContent::class;
  protected $listDataType = '';
  protected $textType = TextContent::class;
  protected $textDataType = '';

  
  public function setList(ListContent $list)
  {
    $this->list = $list;
  }
  
  public function getList()
  {
    return $this->list;
  }
  
  public function setText(TextContent $text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(Section::class, 'Google_Service_Keep_Section');
