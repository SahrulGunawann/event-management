<?php


namespace Google\Service\Dataflow;

class BoundedTrie extends \Google\Collection
{
  protected $collection_key = 'singleton';
  
  public $bound;
  protected $rootType = BoundedTrieNode::class;
  protected $rootDataType = '';
  
  public $singleton;

  
  public function setBound($bound)
  {
    $this->bound = $bound;
  }
  
  public function getBound()
  {
    return $this->bound;
  }
  
  public function setRoot(BoundedTrieNode $root)
  {
    $this->root = $root;
  }
  
  public function getRoot()
  {
    return $this->root;
  }
  
  public function setSingleton($singleton)
  {
    $this->singleton = $singleton;
  }
  
  public function getSingleton()
  {
    return $this->singleton;
  }
}


class_alias(BoundedTrie::class, 'Google_Service_Dataflow_BoundedTrie');
