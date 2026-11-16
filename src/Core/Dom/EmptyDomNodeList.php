<?php
/**
 * @license see LICENSE
 */

namespace Serps\Core\Dom;

class EmptyDomNodeList implements DomNodeListInterface
{

    /**
     * @inheritdoc
     */
    public function hasClass($className)
    {
        return false;
    }

    /**
     * @inheritdoc
     */
    public function hasClasses(array $classNames)
    {
        return false;
    }

    /**
     * @inheritdoc
     */
    public function hasAnyClass(array $classNames)
    {
        return false;
    }

    /**
     * @inheritdoc
     */
    public function item($index)
    {
        return null;
    }

    /**
     * @inheritdoc
     */
    public function getNodeAt($index)
    {
        return new NullDomNode();
    }

    /**
     * @inheritdoc
     */
    public function __get($name)
    {
        if ($name === 'length') {
            return $this->count();
        }
    }

    /**
     * @inheritdoc
     */
    #[\ReturnTypeWillChange]
    public function count()
    {
        return 0;
    }

    /**
     * @inheritdoc
     */
    #[\ReturnTypeWillChange]
    public function current()
    {
        return null;
    }

    /**
     * @inheritdoc
     */
    #[\ReturnTypeWillChange]
    public function next()
    {
        // nothing
    }

    /**
     * @inheritdoc
     */
    #[\ReturnTypeWillChange]
    public function key()
    {
        return null;
    }

    /**
     * @inheritdoc
     */
    #[\ReturnTypeWillChange]
    public function valid()
    {
        return false;
    }

    /**
     * @inheritdoc
     */
    #[\ReturnTypeWillChange]
    public function rewind()
    {
        // nothing
    }
}
