#include "Rectangle.h"

Rectangle::Rectangle(const sf::Vector2f& position, const sf::Vector2f& size) {
    shape.setPosition(position);
    shape.setSize(size);
    shape.setOrigin({size.x / 2.f, size.y / 2.f}); // Set origin to the center
    shape.setFillColor(sf::Color(rand() % 256, rand() % 256, rand() % 256));
}

void Rectangle::draw(sf::RenderWindow& window) const {
    window.draw(shape);
}

sf::FloatRect Rectangle::getBoundingBox() const {
    return shape.getGlobalBounds();
}

void Rectangle::update(const sf::RenderWindow& window) {
    shape.move(velocity);

    // Bounce off window edges
    sf::Vector2f pos = shape.getPosition();
    sf::Vector2f size = shape.getSize();
    sf::Vector2u windowSize = window.getSize();

    if (pos.x - size.x / 2.f < 0 || pos.x + size.x / 2.f > windowSize.x) {
        velocity.x *= -1;
    }
    if (pos.y - size.y / 2.f < 0 || pos.y + size.y / 2.f > windowSize.y) {
        velocity.y *= -1;
    }
}
