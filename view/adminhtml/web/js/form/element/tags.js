/**
 * Slova_Blog — the Tags field of the post form.
 *
 * The tags are one comma-separated value ("recipes, running"), shown as labels. Enter, a comma
 * or leaving the field adds what was typed; existing tags are suggested, the most used first.
 *
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */
define([
    'ko',
    'underscore',
    'Magento_Ui/js/form/element/abstract',
    'mage/translate'
], function (ko, _, Abstract, $t) {
    'use strict';

    // Same rule as Model\TagNames: case, accents, spaces and hyphens do not count.
    function comparable(name) {
        return name.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/[\s_-]+/g, '');
    }

    function tidy(name) {
        return name.replace(/\s+/g, ' ').replace(/^[#\s]+|\s+$/g, '');
    }

    function split(text) {
        return _.compact(_.map(String(text || '').split(','), tidy));
    }

    return Abstract.extend({
        defaults: {
            elementTmpl: 'Slova_Blog/form/element/tags',
            knownTags: [],
            maxSuggestions: 8,
            typed: '',
            isOpen: false,
            active: -1,
            listens: {
                typed: 'onTyped'
            }
        },

        /**
         * @returns {Object} Chainable.
         */
        initObservable: function () {
            this._super().observe(['typed', 'isOpen', 'active']);

            this.names = ko.pureComputed(function () {
                return split(this.value());
            }, this);
            this.suggestions = ko.pureComputed(function () {
                var used = _.map(this.names(), comparable),
                    search = comparable(this.typed());

                return _.first(_.filter(this.knownTags, function (name) {
                    var key = comparable(name);

                    return !_.contains(used, key) && key.indexOf(search) !== -1;
                }), this.maxSuggestions);
            }, this);
            this.isListShown = ko.pureComputed(function () {
                return this.isOpen() && this.suggestions().length > 0;
            }, this);

            return this;
        },

        /**
         * Add a tag, spelled as the existing one when there is one.
         *
         * @param {String} name
         */
        add: function (name) {
            var key = comparable(tidy(name));

            if (key && !_.contains(_.map(this.names(), comparable), key)) {
                name = _.find(this.knownTags, function (known) {
                    return comparable(known) === key;
                }) || tidy(name);
                this.value(this.names().concat(name).join(', '));
            }
        },

        /**
         * @param {String} name
         */
        remove: function (name) {
            this.value(_.without(this.names(), name).join(', '));
        },

        /**
         * Pick a suggestion.
         *
         * @param {String} name
         */
        pick: function (name) {
            this.typed('');
            this.add(name);
        },

        /**
         * Everything before a comma is a finished tag, typed or pasted.
         *
         * @param {String} text
         */
        onTyped: function (text) {
            var parts = String(text).split(',');

            this.active(-1);
            if (parts.length > 1) {
                this.typed(parts.pop().replace(/^\s+/, ''));
                _.each(parts, this.add, this);
            }
        },

        /**
         * @param {Object} component
         * @param {KeyboardEvent} event
         * @returns {Boolean} Whether the key does what it normally does.
         */
        onKeydown: function (component, event) {
            var count = this.suggestions().length;

            switch (event.key) {
                case 'Enter':
                    // Never submits the form.
                    this.pick(this.isListShown() && this.active() >= 0 ?
                        this.suggestions()[this.active()] : this.typed());

                    return false;
                case 'ArrowDown':
                case 'ArrowUp':
                    if (!count) {
                        return true;
                    }
                    this.isOpen(true);
                    this.active((this.active() + (event.key === 'ArrowDown' ? 1 : -1) + count) % count);

                    return false;
                case 'Escape':
                    this.isOpen(false);

                    return true;
                case 'Backspace':
                    if (this.typed() === '' && this.names().length) {
                        this.remove(_.last(this.names()));
                    }

                    return true;
                default:
                    this.isOpen(true);

                    return true;
            }
        },

        /**
         * @returns {Boolean}
         */
        onFocus: function () {
            this.isOpen(true);

            return true;
        },

        /**
         * What was typed and not confirmed is a tag too.
         *
         * @returns {Boolean}
         */
        onBlur: function () {
            this.isOpen(false);
            this.pick(this.typed());

            return true;
        },

        /**
         * @param {String} name
         * @returns {String}
         */
        getRemoveLabel: function (name) {
            return $t('Remove tag: %1').replace('%1', name);
        }
    });
});
