#include "Circle.h"

Circle::Circle(const sf::Vector2f& position, float radius) {
    shape.setPosition(position);
    shape.setRadius(radius);
    shape.setOrigin({radius, radius}); // Set origin to the center for easy positioning
    shape.setFillColor(sf::Color(rand() % 256, rand() % 256, rand() % 256));
}

void Circle::draw(sf::RenderWindow& window) const {
    window.draw(shape);
}

sf::FloatRect Circle::getBoundingBox() const {
    return shape.getGlobalBounds();
}

void Circle::update(const sf::RenderWindow& window) {
    shape.move(velocity);

    // Bounce off window edges
    sf::Vector2f pos = shape.getPosition();
    float radius = shape.getRadius();
    sf::Vector2u windowSize = window.getSize();

    if (pos.x - radius < 0 || pos.x + radius > windowSize.x) {
        velocity.x *= -1;
    }
    if (pos.y - radius < 0 || pos.y + radius > windowSize.y) {
        velocity.y *= -1;
    }
}
