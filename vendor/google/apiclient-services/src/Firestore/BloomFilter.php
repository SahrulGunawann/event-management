<?php


namespace Google\Service\Firestore;

class BloomFilter extends \Google\Model
{
  protected $bitsType = BitSequence::class;
  protected $bitsDataType = '';
  
  public $hashCount;

  
  public function setBits(BitSequence $bits)
  {
    $this->bits = $bits;
  }
  
  public function getBits()
  {
    return $this->bits;
  }
  
  public function setHashCount($hashCount)
  {
    $this->hashCount = $hashCount;
  }
  
  public function getHashCount()
  {
    return $this->hashCount;
  }
}


class_alias(BloomFilter::class, 'Google_Service_Firestore_BloomFilter');
