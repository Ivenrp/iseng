#include "Triangle.h"
#include <cmath>

Triangle::Triangle(const sf::Vector2f& position, float size) {
    shape.setPosition(position);
    shape.setFillColor(sf::Color(rand() % 256, rand() % 256, rand() % 256));

    // Define an equilateral triangle
    shape.setPointCount(3);
    shape.setPoint(0, {size / 2, 0});
    shape.setPoint(1, {size, size * 0.866f}); // 0.866 is approx. sqrt(3)/2
    shape.setPoint(2, {0, size * 0.866f});

    // Set the origin to the center of the shape for proper rotation/positioning
    shape.setOrigin({size / 2, (size * 0.866f) / 2});
}

void Triangle::draw(sf::RenderWindow& window) const {
    window.draw(shape);
}

sf::FloatRect Triangle::getBoundingBox() const {
    return shape.getGlobalBounds();
}

void Triangle::update(const sf::RenderWindow& window) {
    shape.move(velocity);

    // Bounce off window edges
    sf::FloatRect bounds = getBoundingBox();
    sf::Vector2u windowSize = window.getSize();

    if (bounds.position.x < 0 || bounds.position.x + bounds.size.x > windowSize.x) {
        velocity.x *= -1;
    }
    if (bounds.position.y < 0 || bounds.position.y + bounds.size.y > windowSize.y) {
        velocity.y *= -1;
    }
}
