<?php


namespace Google\Service\Spanner;

class PrefixNode extends \Google\Model
{
  
  public $dataSourceNode;
  
  public $depth;
  
  public $endIndex;
  
  public $startIndex;
  
  public $word;

  
  public function setDataSourceNode($dataSourceNode)
  {
    $this->dataSourceNode = $dataSourceNode;
  }
  
  public function getDataSourceNode()
  {
    return $this->dataSourceNode;
  }
  
  public function setDepth($depth)
  {
    $this->depth = $depth;
  }
  
  public function getDepth()
  {
    return $this->depth;
  }
  
  public function setEndIndex($endIndex)
  {
    $this->endIndex = $endIndex;
  }
  
  public function getEndIndex()
  {
    return $this->endIndex;
  }
  
  public function setStartIndex($startIndex)
  {
    $this->startIndex = $startIndex;
  }
  
  public function getStartIndex()
  {
    return $this->startIndex;
  }
  
  public function setWord($word)
  {
    $this->word = $word;
  }
  
  public function getWord()
  {
    return $this->word;
  }
}


class_alias(PrefixNode::class, 'Google_Service_Spanner_PrefixNode');
